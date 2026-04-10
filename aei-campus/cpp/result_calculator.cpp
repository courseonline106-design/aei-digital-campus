/*
 * AEI Digital Campus - Student Result Calculator (C++)
 * This utility calculates grades from marks stored in a file
 * 
 * Compile: g++ -o result_calculator result_calculator.cpp
 * Run: ./result_calculator
 */

#include <iostream>
#include <fstream>
#include <string>
#include <vector>
#include <iomanip>

using namespace std;

// Structure to hold student result data
struct StudentResult {
    string name;
    string rollNumber;
    string subject;
    int marksObtained;
    int totalMarks;
    char grade;
};

// Function to calculate grade based on percentage
char calculateGrade(int marks, int total) {
    if (total == 0) return 'F';
    
    double percentage = (marks * 100.0) / total;
    
    if (percentage >= 90) return 'O';
    else if (percentage >= 80) return 'A+';
    else if (percentage >= 70) return 'A';
    else if (percentage >= 60) return 'B';
    else if (percentage >= 50) return 'C';
    else if (percentage >= 40) return 'D';
    else return 'F';
}

// Function to get remark based on grade
string getRemark(char grade) {
    switch(grade) {
        case 'O': return "Outstanding";
        case 'A+': return "Excellent";
        case 'A': return "Very Good";
        case 'B': return "Good";
        case 'C': return "Average";
        case 'D': return "Pass";
        default: return "Fail";
    }
}

// Function to process input file
vector<StudentResult> processInputFile(const string& filename) {
    vector<StudentResult> results;
    ifstream inputFile(filename);
    
    if (!inputFile.is_open()) {
        cout << "Error: Cannot open input file: " << filename << endl;
        return results;
    }
    
    string line;
    // Skip header line
    getline(inputFile, line);
    
    while (getline(inputFile, line)) {
        if (line.empty()) continue;
        
        StudentResult result;
        size_t pos = 0;
        string token;
        int field = 0;
        
        // Parse CSV line
        while ((pos = line.find(',')) != string::npos || field < 5) {
            token = line.substr(0, pos);
            line.erase(0, pos + 1);
            
            switch(field) {
                case 0: result.name = token; break;
                case 1: result.rollNumber = token; break;
                case 2: result.subject = token; break;
                case 3: result.marksObtained = stoi(token); break;
                case 4: result.totalMarks = stoi(token); break;
            }
            field++;
            
            if (pos == string::npos && field < 5) break;
        }
        // Last field
        if (field == 4) {
            result.totalMarks = stoi(line);
        }
        
        // Calculate grade
        result.grade = calculateGrade(result.marksObtained, result.totalMarks);
        
        results.push_back(result);
    }
    
    inputFile.close();
    return results;
}

// Function to write output file
void writeOutputFile(const vector<StudentResult>& results, const string& filename) {
    ofstream outputFile(filename);
    
    if (!outputFile.is_open()) {
        cout << "Error: Cannot create output file: " << filename << endl;
        return;
    }
    
    // Write header
    outputFile << "Name,Roll Number,Subject,Marks,Total Marks,Percentage,Grade,Remark" << endl;
    
    // Write results
    for (const auto& result : results) {
        double percentage = (result.marksObtained * 100.0) / result.totalMarks;
        outputFile << result.name << ","
                   << result.rollNumber << ","
                   << result.subject << ","
                   << result.marksObtained << ","
                   << result.totalMarks << ","
                   << fixed << setprecision(2) << percentage << ","
                   << result.grade << ","
                   << getRemark(result.grade) << endl;
    }
    
    outputFile.close();
    cout << "Results written to: " << filename << endl;
}

// Function to display results on console
void displayResults(const vector<StudentResult>& results) {
    cout << "\n========================================" << endl;
    cout << "   AEI Digital Campus - Result Sheet   " << endl;
    cout << "========================================\n" << endl;
    
    cout << left << setw(15) << "Name" 
         << setw(15) << "Roll No" 
         << setw(20) << "Subject"
         << setw(10) << "Marks"
         << setw(10) << "Grade"
         << setw(15) << "Remark" << endl;
    
    cout << string(85, '-') << endl;
    
    for (const auto& result : results) {
        cout << left << setw(15) << result.name
             << setw(15) << result.rollNumber
             << setw(20) << result.subject
             << setw(10) << (to_string(result.marksObtained) + "/" + to_string(result.totalMarks))
             << setw(10) << result.grade
             << setw(15) << getRemark(result.grade) << endl;
    }
    
    cout << string(85, '-') << endl;
    cout << "Total Records: " << results.size() << endl;
}

// Function to generate summary statistics
void generateSummary(const vector<StudentResult>& results) {
    cout << "\n========== SUMMARY STATISTICS ==========" << endl;
    
    int totalStudents = results.size();
    int passed = 0, failed = 0;
    int totalMarksObtained = 0, totalMaxMarks = 0;
    
    for (const auto& result : results) {
        if (result.grade != 'F') {
            passed++;
        } else {
            failed++;
        }
        totalMarksObtained += result.marksObtained;
        totalMaxMarks += result.totalMarks;
    }
    
    double overallPercentage = (totalMaxMarks > 0) ? (totalMarksObtained * 100.0) / totalMaxMarks : 0;
    double passPercentage = (totalStudents > 0) ? (passed * 100.0) / totalStudents : 0;
    
    cout << "Total Students: " << totalStudents << endl;
    cout << "Passed: " << passed << endl;
    cout << "Failed: " << failed << endl;
    cout << "Pass Percentage: " << fixed << setprecision(2) << passPercentage << "%" << endl;
    cout << "Overall Average: " << fixed << setprecision(2) << overallPercentage << "%" << endl;
    cout << "========================================" << endl;
}

int main() {
    cout << "========================================" << endl;
    cout << "  AEI Digital Campus - Result Calculator" << endl;
    cout << "          (C++ Utility Program)" << endl;
    cout << "========================================" << endl;
    
    string inputFile = "input_marks.txt";
    string outputFile = "output_results.txt";
    
    // Check if input file exists
    ifstream testFile(inputFile);
    if (!testFile.is_open()) {
        // Create sample input file
        cout << "\nCreating sample input file: " << inputFile << endl;
        ofstream sampleFile(inputFile);
        sampleFile << "Name,Roll Number,Subject,Marks,Total Marks" << endl;
        sampleFile << "Amit Das,CSE2021001,Data Structures,78,100" << endl;
        sampleFile << "Priya Singh,CSE2021002,Data Structures,92,100" << endl;
        sampleFile << "Rahul Borgohain,ECE2020015,Digital Electronics,85,100" << endl;
        sampleFile << "Amit Das,CSE2021001,DBMS,88,100" << endl;
        sampleFile << "Priya Singh,CSE2021002,DBMS,95,100" << endl;
        sampleFile.close();
        cout << "Sample file created successfully!" << endl;
    }
    testFile.close();
    
    // Process input file
    cout << "\nProcessing input file: " << inputFile << endl;
    vector<StudentResult> results = processInputFile(inputFile);
    
    if (results.empty()) {
        cout << "No data found in input file." << endl;
        return 1;
    }
    
    // Display results on console
    displayResults(results);
    
    // Generate summary
    generateSummary(results);
    
    // Write output file
    writeOutputFile(results, outputFile);
    
    cout << "\nProcess completed successfully!" << endl;
    
    return 0;
}
